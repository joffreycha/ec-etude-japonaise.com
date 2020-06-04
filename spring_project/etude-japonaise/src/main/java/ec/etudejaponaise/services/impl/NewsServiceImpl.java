package ec.etudejaponaise.services.impl;

import java.util.List;
import java.util.Optional;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import ec.etudejaponaise.models.News;
import ec.etudejaponaise.repositories.NewsRepository;
import ec.etudejaponaise.services.NewService;

@Service
public class NewsServiceImpl implements NewService {

	@Autowired private NewsRepository newsRepository;

	@Override
	public News save(News n) {
		return this.newsRepository.save(n);
	}
	
	@Override
	public List<News> findAll() {
		return this.newsRepository.findAll();
	}

	@Override
	public News findById(Long id) {
		System.out.println("id = " + id);
		System.out.println("début service");
		 Optional<News> optN = this.newsRepository.findById(id);
		 if (!optN.isPresent())
		 {
			 System.out.println("opt null");
			 throw new ec.etudejaponaise.exceptions.NotFoundException(id, News.class.getSimpleName());
		 }
		
		 System.out.println("contenu récupéré = " + optN.get());
		 
		 return optN.get();
	}

	@Override
	public News update(News n) {
		return this.newsRepository.save(n);
	}

	@Override
	public void deleteById(Long id) {
		News n = this.findById(id);
		this.newsRepository.delete(n);
	}

	
	
}
