package ec.etudejaponaise.services.impl;

import java.util.Optional;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.stereotype.Service;

import ec.etudejaponaise.models.News;
import ec.etudejaponaise.models.Publication;
import ec.etudejaponaise.repositories.PublicationRepository;
import ec.etudejaponaise.services.PublicationService;

@Service
public class PublicationServiceImpl implements PublicationService {

	@Autowired private PublicationRepository publicationRepository;

	@Override
	public Publication save(Publication p) {
		return this.publicationRepository.save(p);
	}
	
	@Override
	public Page<Publication> findPartial(int page, String keyword) {
		return this.publicationRepository.findByTitleContainsOrAuthorContainsOrSummaryContains(keyword, keyword, keyword, PageRequest.of(page, 5, Sort.by(Sort.Direction.DESC, "year")));
	}

	@Override
	public Publication findById(Long id) {
		 Optional<Publication> optP = this.publicationRepository.findById(id);
		 if (!optP.isPresent())
		 {
			 System.out.println("opt null");
			 throw new ec.etudejaponaise.exceptions.NotFoundException(id, News.class.getSimpleName());
		 }
				 
		 return optP.get();
	}

	@Override
	public Publication update(Publication p) {
		return this.publicationRepository.save(p);
	}

	@Override
	public void deleteById(Long id) {
		Publication p = this.findById(id);
		this.publicationRepository.delete(p);
	}

	
	
}
