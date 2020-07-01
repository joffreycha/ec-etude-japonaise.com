package ec.etudejaponaise.services.impl;

import java.util.Optional;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.stereotype.Service;

import ec.etudejaponaise.models.Stage;
import ec.etudejaponaise.repositories.StageRepository;
import ec.etudejaponaise.services.StageService;

@Service
public class StageServiceImpl implements StageService {

	@Autowired private StageRepository stageRepository;

	@Override
	public Stage save(Stage s) {
		return this.stageRepository.save(s);
	}
	
	@Override
	public Page<Stage> findPartial(int page) {
		return this.stageRepository.findAll(PageRequest.of(page, 5, Sort.by(Sort.Direction.DESC, "dateTo")));
	}

	@Override
	public Stage findById(Long id) {
		 Optional<Stage> optS = this.stageRepository.findById(id);
		 if (!optS.isPresent())
		 {
			 throw new ec.etudejaponaise.exceptions.NotFoundException(id, Stage.class.getSimpleName());
		 }
				 
		 return optS.get();
	}

	@Override
	public Stage update(Stage s) {
		return this.stageRepository.save(s);
	}

	@Override
	public void deleteById(Long id) {
		Stage s = this.findById(id);
		this.stageRepository.delete(s);
	}

	
	
}
